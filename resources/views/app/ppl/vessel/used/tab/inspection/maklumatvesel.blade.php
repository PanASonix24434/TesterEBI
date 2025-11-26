
<style>
    /* Hide the native file input */
    input[type="file"] {
        display: none;
    }

    .file-upload {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .file-label {
        background-color: #0d6efd;
        color: #fff;
        padding: 6px 12px;
        border-radius: 4px;
        cursor: pointer;
    }

    .file-text {
        font-size: 0.9rem;
        color: #6c757d;
    }
</style>
<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="inspection-maklumat" role="tabpanel" aria-labelledby="inspection-maklumat-tab">

    <form id="maklumat_vesel" action="POST">
        <input type="hidden" name="form_type" value="maklumat_vesel">
        <div class="row">
            <div class="row">
                <div class="col-12 mb-2">
                    <label class="form-label text-primary">Paku Penanda Lebar</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <label for="paku_penanda" class="form-label me-3">Paku Penanda lebar:</label>
                            <select class="form-select select2bs5" name="paku_penanda[lebar]" id="paku_penanda" style="width: 40%;" @if(!empty($readonly)) disabled @endif>
                                <option value="">Sila Pilih</option>
                                <option value="Ada" {{ $form?->InspectionVessel?->paku_penanda['lebar'] == 'Ada' ? 'selected' : '' }}>Ada</option>
                                <option value="Tiada" {{ $form?->InspectionVessel?->paku_penanda['lebar'] == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                            </select>
                        </div>
                        <span id="paku_penanda_lebar_error" class="text-danger" role="alert">
                            @error('paku_penanda_lebar')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                        <hr>
                        <textarea class="form-control" name="paku_penanda[ulasan]" id="paku_penanda_ulasan" placeholder="Masukkan Ulasan" rows="3" @if(!empty($readonly)) disabled @endif>{{ $form?->InspectionVessel?->paku_penanda['ulasan'] }}</textarea>
                        <span id="paku_penanda_ulasan_error" class="text-danger" role="alert">
                            @error('paku_penanda_ulasan')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-2">
                    <label class="form-label text-primary">Rumah Kemudi</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <label for="cat_betul" class="form-label me-3">Dicat dengan betul:</label>
                            <select class="form-select select2bs5" name="rumah_kemudi[cat_betul]" id="cat_betul" style="width: 40%;" @if(!empty($readonly)) disabled @endif>
                                <option value="">Sila Pilih</option>
                                <option value="Ya" {{ $form?->InspectionVessel?->rumah_kemudi['cat_betul'] == 'Ya' ? 'selected' : '' }}>Ya</option>
                                <option value="Tidak" {{ $form?->InspectionVessel?->rumah_kemudi['cat_betul'] == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            </select>
                        </div>
                        <span id="rumah_kemudi_cat_betul_error" class="text-danger" role="alert">
                            @error('rumah_kemudi_cat_betul')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                        <hr>
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <label for="cat_terang" class="form-label me-3">Dicat dengan terang:</label>
                            <select class="form-select select2bs5" name="rumah_kemudi[cat_terang]"  style="width: 40%;" @if(!empty($readonly)) disabled @endif>
                                <option value="">Sila Pilih</option>
                                <option value="Ya" {{ $form?->InspectionVessel?->rumah_kemudi['cat_terang'] == 'Ya' ? 'selected' : '' }}>Ya</option>
                                <option value="Tidak" {{ $form?->InspectionVessel?->rumah_kemudi['cat_terang'] == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            </select>
                        </div>
                        <span id="rumah_kemudi_cat_terang_error" class="text-danger" role="alert">
                            @error('rumah_kemudi_cat_terang')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                        <hr>
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <label  class="form-label me-3">Kod Zon:</label>
                            <select class="form-select select2bs5" name="rumah_kemudi[kod_zon]" style="width: 40%;" @if(!empty($readonly)) disabled @endif>
                                <option value="">Sila Pilih</option>
                                <option value="A" {{ $form?->InspectionVessel?->rumah_kemudi['kod_zon'] == 'A' ? 'selected' : '' }}>A</option>
                                <option value="B" {{ $form?->InspectionVessel?->rumah_kemudi['kod_zon'] == 'B' ? 'selected' : '' }}>B</option>
                                <option value="C" {{ $form?->InspectionVessel?->rumah_kemudi['kod_zon'] == 'C' ? 'selected' : '' }}>C</option>
                                <option value="C2" {{ $form?->InspectionVessel?->rumah_kemudi['kod_zon'] == 'C2' ? 'selected' : '' }}>C2</option>
                                <option value="C3" {{ $form?->InspectionVessel?->rumah_kemudi['kod_zon'] == 'C3' ? 'selected' : '' }}>C3</option>
                                <option value="SKL" {{ $form?->InspectionVessel?->rumah_kemudi['kod_zon'] == 'SKL' ? 'selected' : '' }}>SKL</option>
                                <option value="P" {{ $form?->InspectionVessel?->rumah_kemudi['kod_zon'] == 'P' ? 'selected' : '' }}>P</option>
                            </select>
                        </div>
                        <span id="rumah_kemudi_kod_zon_error" class="text-danger" role="alert">
                            @error('rumah_kemudi_kod_zon')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                        <hr>
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <label  class="form-label me-3">Di Atas Bumbung:</label>
                            <select class="form-select select2bs5" name="rumah_kemudi[atas_bumbung]"  style="width: 40%;" @if(!empty($readonly)) disabled @endif>
                                <option value="">Sila Pilih</option>
                                <option value="Ya" {{ $form?->InspectionVessel?->rumah_kemudi['atas_bumbung'] == 'Ya' ? 'selected' : '' }}>Ya</option>
                                <option value="Tidak" {{ $form?->InspectionVessel?->rumah_kemudi['atas_bumbung'] == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            </select>
                        </div>
                        <span id="rumah_kemudi_atas_bumbung_error" class="text-danger" role="alert">
                            @error('rumah_kemudi_atas_bumbung')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                        <hr>
                        <textarea class="form-control" name="rumah_kemudi[ulasan]"  placeholder="Masukkan Ulasan" rows="3" @if(!empty($readonly)) disabled @endif>{{ $form?->InspectionVessel?->rumah_kemudi['ulasan'] }}</textarea>
                        <span id="rumah_kemudi_ulasan_error" class="text-danger" role="alert">
                            @error('rumah_kemudi_ulasan')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-2">
                    <label class="form-label text-primary">Tanda Penukul Besi</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <label  class="form-label me-3">Tanda Di Bahagian Besi:</label>
                            <select class="form-select select2bs5" name="tanda_penukul_besi[bahagian_besi]"  style="width: 40%;" @if(!empty($readonly)) disabled @endif>
                                <option value="">Sila Pilih</option>
                                <option value="Ya" {{ $form?->InspectionVessel?->tanda_penukul_besi['bahagian_besi'] == 'Ya' ? 'selected' : '' }}>Ya</option>
                                <option value="Tidak" {{ $form?->InspectionVessel?->tanda_penukul_besi['bahagian_besi'] == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            </select>
                        </div>
                        <span id="tanda_penukul_besi_bahagian_besi_error" class="text-danger" role="alert">
                            @error('tanda_penukul_besi_bahagian_besi')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                        <hr>
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <label  class="form-label me-3">Huruf Kod Tanda:</label>
                            <input type="text" class="form-control"  name="tanda_penukul_besi[kod]" style="width: 40%" value="{{ $form?->InspectionVessel?->tanda_penukul_besi['kod'] }}" @if(!empty($readonly)) disabled @endif>
                        </div>
                        <span id="tanda_penukul_besi_kod_error" class="text-danger" role="alert">
                            @error('tanda_penukul_besi_kod')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                        <hr>
                        <textarea class="form-control" name="tanda_penukul_besi[ulasan]"  placeholder="Masukkan Ulasan" rows="3" @if(!empty($readonly)) disabled @endif>{{ $form?->InspectionVessel?->tanda_penukul_besi['ulasan']  }}</textarea>
                        <span id="tanda_penukul_besi_ulasan_error" class="text-danger" role="alert">
                            @error('tanda_penukul_besi_ulasan')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-2">
                    <label class="form-label text-primary">No. Pendaftaran Vesel</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <label  class="form-label me-3">Ditebuk:</label>
                            <select class="form-select select2bs5" name="no_pendaftaran_vesel[tebuk]"  style="width: 40%;" @if(!empty($readonly)) disabled @endif>
                                <option value="">Sila Pilih</option>
                                <option value="Ya" {{ $form?->InspectionVessel?->no_pendaftaran_vesel['tebuk'] == 'Ya' ? 'selected' : '' }}>Ya</option>
                                <option value="Tidak" {{ $form?->InspectionVessel?->no_pendaftaran_vesel['tebuk'] == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            </select>
                        </div>
                        <span id="no_pendaftaran_vesel_tebuk_error" class="text-danger" role="alert">
                            @error('no_pendaftaran_vesel_tebuk')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                        <hr>
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <label  class="form-label me-3">Dicat Dengan terang:</label>
                            <select class="form-select select2bs5" name="no_pendaftaran_vesel[cat_terang]"  style="width: 40%;" @if(!empty($readonly)) disabled @endif>
                                <option value="">Sila Pilih</option>
                                <option value="Ya" {{ $form?->InspectionVessel?->no_pendaftaran_vesel['cat_terang'] == 'Ya' ? 'selected' : '' }}>Ya</option>
                                <option value="Tidak" {{ $form?->InspectionVessel?->no_pendaftaran_vesel['cat_terang'] == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            </select>
                        </div>
                        <span id="no_pendaftaran_vesel_cat_terang_error" class="text-danger" role="alert">
                            @error('no_pendaftaran_vesel_cat_terang')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                        <hr>
                        <textarea class="form-control" name="no_pendaftaran_vesel[ulasan]"  placeholder="Masukkan Ulasan" rows="3" @if(!empty($readonly)) disabled @endif>{{ $form?->InspectionVessel?->no_pendaftaran_vesel['ulasan'] }}</textarea>
                        <span id="no_pendaftaran_vesel_ulasan_error" class="text-danger" role="alert">
                            @error('no_pendaftaran_vesel_ulasan')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 mb-2">
                    <label class="form-label text-primary">Quick Response (QR) Code</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <label  class="form-label me-3">Dipasang:</label>
                            <select class="form-select select2bs5" name="qr_code[pasang]"  style="width: 40%;" @if(!empty($readonly)) disabled @endif>
                                <option value="">Sila Pilih</option>
                                <option value="Ya" {{ $form?->InspectionVessel?->qr_code['pasang'] == 'Ya' ? 'selected' : '' }}>Ya</option>
                                <option value="Tidak" {{ $form?->InspectionVessel?->qr_code['pasang'] == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            </select>
                        </div>
                        <span id="qr_code_pasang_error" class="text-danger" role="alert">
                            @error('qr_code_pasang')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                        <hr>
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <label  class="form-label me-3">Imbasan:</label>
                            <select class="form-select select2bs5" name="qr_code[imbasan]"  style="width: 40%;" @if(!empty($readonly)) disabled @endif>
                                <option value="">Sila Pilih</option>
                                <option value="Berfungsi" {{ $form?->InspectionVessel?->qr_code['imbasan'] == 'Berfungsi' ? 'selected' : '' }}>Berfungsi</option>
                                <option value="Tidak Berfungsi" {{ $form?->InspectionVessel?->qr_code['imbasan'] == 'Tidak Berfungsi"' ? 'selected' : '' }}>Tidak Berfungsi</option>
                            </select>
                        </div>
                        <span id="qr_code_imbasan_error" class="text-danger" role="alert">
                            @error('qr_code_imbasan')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                        <hr>
                        <textarea class="form-control" name="qr_code[ulasan]"  placeholder="Masukkan Ulasan" rows="3" @if(!empty($readonly)) disabled @endif>{{ $form?->InspectionVessel?->qr_code['ulasan'] }}</textarea>
                        <span id="qr_code_ulasan_error" class="text-danger" role="alert">
                            @error('qr_code_ulasan')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 mb-2">
                    <label class="form-label text-primary">(Untuk Vesel Pukat Tunda Berlesen Sahaja)</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <label  class="form-label me-3">Jalur Putih di rumah Kemudi:</label>
                            <select class="form-select select2bs5" name="tunda_berlesen[putih_kemudi]"  style="width: 40%;" @if(!empty($readonly)) disabled @endif>
                                <option value="">Sila Pilih</option>
                                <option value="Ada" {{ $form?->InspectionVessel?->tunda_berlesen['putih_kemudi'] == 'Ada' ? 'selected' : '' }}>Ada</option>
                                <option value="Tiada" {{ $form?->InspectionVessel?->tunda_berlesen['putih_kemudi'] == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                            </select>
                        </div>
                        <span id="tunda_berlesen_putih_kemudi_error" class="text-danger" role="alert">
                            @error('tunda_berlesen_putih_kemudi')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                        <hr>
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <label  class="form-label me-3">Dicat Dengan Terang:</label>
                            <select class="form-select select2bs5" name="tunda_berlesen[cat_terang]"  style="width: 40%;" @if(!empty($readonly)) disabled @endif>
                                <option value="">Sila Pilih</option>
                                <option value="Ya" {{ $form?->InspectionVessel?->tunda_berlesen['cat_terang'] == 'Ya' ? 'selected' : '' }}>Ya</option>
                                <option value="Tidak" {{ $form?->InspectionVessel?->tunda_berlesen['cat_terang'] == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            </select>
                        </div>
                        <span id="tunda_berlesen_cat_terang_error" class="text-danger" role="alert">
                            @error('tunda_berlesen_cat_terang')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                        <hr>
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <label  class="form-label me-3">Bilangan Net Drum:</label>
                            <input type="text" class="form-control " name="tunda_berlesen[bilangan_net_drum]" style="width:40%" value="{{$form?->InspectionVessel?->tunda_berlesen['bilangan_net_drum']}}" @if(!empty($readonly)) disabled @endif>
                        </div>
                        <span id="tunda_berlesen_bilangan_net_drum_error" class="text-danger" role="alert">
                            @error('tunda_berlesen_bilangan_net_drum')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                        <hr>
                        <textarea class="form-control" name="tunda_berlesen[ulasan]"  placeholder="Masukkan Ulasan" rows="3" @if(!empty($readonly)) disabled @endif>{{ $form?->InspectionVessel?->qr_code['ulasan'] }}</textarea>
                        <span id="tunda_berlesen_ulasan_error" class="text-danger" role="alert">
                            @error('tunda_berlesen_ulasan')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 mb-2">
                    <label class="form-label text-primary">Ukuran Dimensi Vesel (UDV)</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead class="">
                            <tr>
                                <th>Saiz</th>
                                <th>Semasa Periksa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Panjang (m)</td>
                                <td>
                                    <input type="text" class="form-control"  id="panjang" name="ukuran_dimensi_vesel[panjang]" oninput="calculateMuatan()" value="{{ $form?->InspectionVessel?->ukuran_dimensi_vesel['panjang'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_dimensi_vesel_panjang_error" class="text-danger" role="alert">
                                        @error('ukuran_dimensi_vesel_panjang')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>Lebar (m)</td>
                                <td>
                                    <input type="text" class="form-control" id="lebar" name="ukuran_dimensi_vesel[lebar]" oninput="calculateMuatan()" value="{{ $form?->InspectionVessel?->ukuran_dimensi_vesel['lebar'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_dimensi_vesel_lebar_error" class="text-danger" role="alert">
                                        @error('ukuran_dimensi_vesel_lebar')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>Dalam (m)</td>
                                <td>
                                    <input type="text" class="form-control" id="dalam" name="ukuran_dimensi_vesel[dalam]" oninput="calculateMuatan()" value="{{ $form?->InspectionVessel?->ukuran_dimensi_vesel['dalam'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_dimensi_vesel_dalam_error" class="text-danger" role="alert">
                                        @error('ukuran_dimensi_vesel_dalam')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>Muatan (GRT)</td>
                                <td>
                                    <input type="text" class="form-control" name="ukuran_dimensi_vesel[muatan]" id="muatan" readonly value="{{ $form?->InspectionVessel?->ukuran_dimensi_vesel['muatan']  }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_dimensi_vesel_muatan_error" class="text-danger" role="alert" >
                                        @error('ukuran_dimensi_vesel_muatan')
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
                    <label class="form-label text-primary">Ukuran Geometri Vesel (UGV)</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead class="">
                            <tr>
                                <th>Saiz</th>
                                <th>Semasa Periksa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>A</td>
                                <td>
                                    <input type="text" class="form-control" name="ukuran_geometri_vesel[a]" value="{{ $form?->InspectionVessel?->ukuran_geometri_vesel['a']  }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_geometri_vesel_a_error" class="text-danger" role="alert">
                                        @error('ukuran_geometri_vesel_a')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>B</td>
                                <td>
                                    <input type="text" class="form-control" name="ukuran_geometri_vesel[b]" value="{{ $form?->InspectionVessel?->ukuran_geometri_vesel['b']  }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_geometri_vesel_b_error" class="text-danger" role="alert">
                                        @error('ukuran_geometri_vesel_b')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>C</td>
                                <td>
                                    <input type="text" class="form-control" name="ukuran_geometri_vesel[c]" value="{{ $form?->InspectionVessel?->ukuran_geometri_vesel['c']  }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_geometri_vesel_c_error" class="text-danger" role="alert">
                                        @error('ukuran_geometri_vesel_c')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>D</td>
                                <td>
                                    <input type="text" class="form-control" name="ukuran_geometri_vesel[d]" value="{{ $form?->InspectionVessel?->ukuran_geometri_vesel['d']  }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_geometri_vesel_d_error" class="text-danger" role="alert">
                                        @error('ukuran_geometri_vesel_d')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>E</td>
                                <td>
                                    <input type="text" class="form-control" name="ukuran_geometri_vesel[e]" value="{{ $form?->InspectionVessel?->ukuran_geometri_vesel['e']  }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_geometri_vesel_e_error" class="text-danger" role="alert">
                                        @error('ukuran_geometri_vesel_e')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>F</td>
                                <td>
                                    <input type="text" class="form-control" name="ukuran_geometri_vesel[f]" value="{{ $form?->InspectionVessel?->ukuran_geometri_vesel['f']  }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_geometri_vesel_f_error" class="text-danger" role="alert">
                                        @error('ukuran_geometri_vesel_f')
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
                    <label class="form-label text-primary">Gambar Vesel</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="mb-3 d-flex justify-content-between align-items-end">
                        <label class="form-label me-3 mb-0" style="width: 30%;">Gambar Sisi Kiri</label>
                        @if ($readonly)
                            <div class="file-upload">
                                <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_vesel[sisi_kiri]','download'=>'1'])  }}" 
                                class="btn btn-primary btn-sm">
                                    <i class="fas fa-download"></i> Muat Turun
                                </a>
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                    onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_vesel[sisi_kiri]']) }}',this)">
                                    <i class="fas fa-search"></i> Lihat
                                </button>
                            </div>
                        @else
                            <div class="file-upload">
                                <label for="gambar_vesel_sisi_kiri" class="file-label">Pilih Fail</label>
                                <span id="gambar_vesel_sisi_kiri_text" class="file-text">Tiada Fail Dipilih</span>
                            </div>
                            <input type="file" id="gambar_vesel_sisi_kiri" name="gambar_vesel[sisi_kiri]" accept="image/*" onchange="showFileName(this)">
                        @endif
                    </div>
                    <span id="gambar_vesel_sisi_kiri_error" class="text-danger" role="alert">
                        @error('gambar_vesel_sisi_kiri')
                            <strong>{{ $message }}</strong>
                        @enderror
                    </span>

                    <div class="mb-3 d-flex justify-content-between align-items-end">
                        <label class="form-label me-3 mb-0" style="width: 30%;">Gambar Keseluruhan</label>
                        @if ($readonly)
                            <div class="file-upload">
                                <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_vesel[sisi_kiri]','download'=>'1'])  }}" 
                                class="btn btn-primary btn-sm">
                                    <i class="fas fa-download"></i> Muat Turun
                                </a>
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                    onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_vesel[sisi_kiri]']) }}',this)">
                                    <i class="fas fa-search"></i> Lihat
                                </button>
                            </div>
                        @else
                            <div class="file-upload">
                                <label for="gambar_vesel_keseluruhan" class="file-label">Pilih Fail</label>
                                <span id="gambar_vesel_keseluruhan_text" class="file-text">Tiada Fail Dipilih</span>
                            </div>
                            <input type="file" id="gambar_vesel_keseluruhan" name="gambar_vesel[keseluruhan]" accept="image/*" onchange="showFileName(this)">
                        @endif
                    </div>
                    <span id="gambar_vesel_keseluruhan_error" class="text-danger" role="alert">
                        @error('gambar_vesel_keseluruhan')
                            <strong>{{ $message }}</strong>
                        @enderror
                    </span>

                    <div class="mb-3 d-flex justify-content-between align-items-end">
                        <label class="form-label me-3 mb-0" style="width: 30%;">Gambar Sisi Kanan</label>
                        @if ($readonly)
                            <div class="file-upload">
                                <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_vesel[sisi_kanan]','download'=>'1'])  }}" 
                                class="btn btn-primary btn-sm">
                                    <i class="fas fa-download"></i> Muat Turun
                                </a>
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                    onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_vesel[sisi_kanan]']) }}',this)">
                                    <i class="fas fa-search"></i> Lihat
                                </button>
                            </div>
                        @else
                            <div class="file-upload">
                                <label for="gambar_vesel_sisi_kanan" class="file-label">Pilih Fail</label>
                                <span id="gambar_vesel_sisi_kanan_text" class="file-text">Tiada Fail Dipilih</span>
                            </div>
                            <input type="file" id="gambar_vesel_sisi_kanan" name="gambar_vesel[sisi_kanan]" accept="image/*" onchange="showFileName(this)">
                        @endif
                    </div>
                    <span id="gambar_vesel_sisi_kanan_error" class="text-danger" role="alert">
                        @error('gambar_vesel_sisi_kanan')
                            <strong>{{ $message }}</strong>
                        @enderror
                    </span>

                    <div class="mb-3 d-flex justify-content-between align-items-end">
                        <label class="form-label me-3 mb-0" style="width: 30%;">Gambar Hadapan</label>
                        @if ($readonly)
                            <div class="file-upload">
                                <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_vesel[hadapan]','download'=>'1'])  }}" 
                                class="btn btn-primary btn-sm">
                                    <i class="fas fa-download"></i> Muat Turun
                                </a>
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                    onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_vesel[hadapan]']) }}',this)">
                                    <i class="fas fa-search"></i> Lihat
                                </button>
                            </div>
                        @else
                            <div class="file-upload">
                                <label for="gambar_vesel_hadapan" class="file-label">Pilih Fail</label>
                                <span id="gambar_vesel_hadapan_text" class="file-text">Tiada Fail Dipilih</span>
                            </div>
                            <input type="file" id="gambar_vesel_hadapan" name="gambar_vesel[hadapan]" accept="image/*" onchange="showFileName(this)">
                        @endif
                    </div>
                    <span id="gambar_vesel_hadapan_error" class="text-danger" role="alert">
                        @error('gambar_vesel_hadapan')
                            <strong>{{ $message }}</strong>
                        @enderror
                    </span>

                    <div class="mb-3 d-flex justify-content-between align-items-end">
                        <label class="form-label me-3 mb-0" style="width: 30%;">Gambar Belakang</label>
                        @if ($readonly)
                            <div class="file-upload">
                                <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_vesel[belakang]','download'=>'1'])  }}" 
                                class="btn btn-primary btn-sm">
                                    <i class="fas fa-download"></i> Muat Turun
                                </a>
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                    onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_vesel[belakang]']) }}',this)">
                                    <i class="fas fa-search"></i> Lihat
                                </button>
                            </div>
                        @else
                            <div class="file-upload">
                                <label for="gambar_vesel_belakang" class="file-label">Pilih Fail</label>
                                <span id="gambar_vesel_belakang_text" class="file-text">Tiada Fail Dipilih</span>
                            </div>
                            <input type="file" id="gambar_vesel_belakang" name="gambar_vesel[belakang]" accept="image/*" onchange="showFileName(this)">
                        @endif
                    </div>
                    <span id="gambar_vesel_belakang_error" class="text-danger" role="alert">
                        @error('gambar_vesel_belakang')
                            <strong>{{ $message }}</strong>
                        @enderror
                    </span>
                </div>
            </div>
            
        </div>


        
    </form>

    @if(!$readonly)
        <div class="d-flex justify-content-center gap-3 mt-4">
            <button type="button" class="btn btn-info btn-sm" onclick="nextTab('inspection-user-tab')">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            
            <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('inspection-enjin-tab')"> 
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

    function showFileName(input) {
        let text = document.getElementById(input.id + "_text");
        if (input.files.length > 0) {
            text.textContent = input.files[0].name;
        } else {
            text.textContent = "Tiada Fail Dipilih";
        }
    }

    function calculateMuatan() {
        let panjang = parseFloat(document.getElementById("panjang").value) || 0;
        let lebar   = parseFloat(document.getElementById("lebar").value) || 0;
        let dalam   = parseFloat(document.getElementById("dalam").value) || 0;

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

