
<style>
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
                    <label class="form-label text-primary">1. Paku Penanda Lebar</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <table class="table table-borderless align-middle">
                        <tbody>
                            <tr>
                                <td class="table-primary w-40">
                                    <label for="paku_penanda" class="form-label mb-0">
                                        Paku Penanda Lebar <span class="text-danger">*</span>:
                                    </label>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="paku_penanda[lebar]" id="paku_penanda" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $inspection?->Vessel?->paku_penanda['lebar'] == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $inspection?->Vessel?->paku_penanda['lebar'] == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="paku_penanda_lebar_error" class="text-danger d-block mt-1" role="alert">
                                        @error('paku_penanda_lebar')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" class="table-primary">
                                    <textarea class="form-control" name="paku_penanda[ulasan]" id="paku_penanda_ulasan" placeholder="Masukkan Ulasan" rows="3" @if(!empty($readonly)) disabled @endif>{{ $inspection?->Vessel?->paku_penanda['ulasan'] }}</textarea>
                                    <span id="paku_penanda_ulasan_error" class="text-danger d-block mt-1" role="alert">
                                        @error('paku_penanda_ulasan')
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
                    <label class="form-label text-primary">2. Rumah Kemudi</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <table class="table table-borderless align-middle">
                        <tbody>
                            <tr>
                                <td class="table-primary w-40" style="width: 40%;">
                                    <label for="cat_betul" class="form-label mb-0">
                                        Dicat dengan betul <span class="text-danger">*</span>:
                                    </label>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="rumah_kemudi[cat_betul]" id="cat_betul" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ya" {{ $inspection?->Vessel?->rumah_kemudi['cat_betul'] == 'Ya' ? 'selected' : '' }}>Ya</option>
                                        <option value="Tidak" {{ $inspection?->Vessel?->rumah_kemudi['cat_betul'] == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                    </select>
                                    <span id="rumah_kemudi_cat_betul_error" class="text-danger d-block mt-1" role="alert">
                                        @error('rumah_kemudi_cat_betul')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-primary">
                                    <label for="cat_terang" class="form-label mb-0">
                                        Dicat dengan terang <span class="text-danger">*</span>:
                                    </label>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="rumah_kemudi[cat_terang]" id="cat_terang" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ya" {{ $inspection?->Vessel?->rumah_kemudi['cat_terang'] == 'Ya' ? 'selected' : '' }}>Ya</option>
                                        <option value="Tidak" {{ $inspection?->Vessel?->rumah_kemudi['cat_terang'] == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                    </select>
                                    <span id="rumah_kemudi_cat_terang_error" class="text-danger d-block mt-1" role="alert">
                                        @error('rumah_kemudi_cat_terang')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-primary">
                                    <label class="form-label mb-0">
                                        Kod Zon <span class="text-danger">*</span>:
                                    </label>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="rumah_kemudi[kod_zon]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="A" {{ $inspection?->Vessel?->rumah_kemudi['kod_zon'] == 'A' ? 'selected' : '' }}>A</option>
                                        <option value="B" {{ $inspection?->Vessel?->rumah_kemudi['kod_zon'] == 'B' ? 'selected' : '' }}>B</option>
                                        <option value="C" {{ $inspection?->Vessel?->rumah_kemudi['kod_zon'] == 'C' ? 'selected' : '' }}>C</option>
                                        <option value="C2" {{ $inspection?->Vessel?->rumah_kemudi['kod_zon'] == 'C2' ? 'selected' : '' }}>C2</option>
                                        <option value="C3" {{ $inspection?->Vessel?->rumah_kemudi['kod_zon'] == 'C3' ? 'selected' : '' }}>C3</option>
                                        <option value="SKL" {{ $inspection?->Vessel?->rumah_kemudi['kod_zon'] == 'SKL' ? 'selected' : '' }}>SKL</option>
                                        <option value="P" {{ $inspection?->Vessel?->rumah_kemudi['kod_zon'] == 'P' ? 'selected' : '' }}>P</option>
                                    </select>
                                    <span id="rumah_kemudi_kod_zon_error" class="text-danger d-block mt-1" role="alert">
                                        @error('rumah_kemudi_kod_zon')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-primary">
                                    <label class="form-label mb-0">
                                        Di atas bumbung <span class="text-danger">*</span>:
                                    </label>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="rumah_kemudi[atas_bumbung]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ya" {{ $inspection?->Vessel?->rumah_kemudi['atas_bumbung'] == 'Ya' ? 'selected' : '' }}>Ya</option>
                                        <option value="Tidak" {{ $inspection?->Vessel?->rumah_kemudi['atas_bumbung'] == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                    </select>
                                    <span id="rumah_kemudi_atas_bumbung_error" class="text-danger d-block mt-1" role="alert">
                                        @error('rumah_kemudi_atas_bumbung')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td colspan="2" class="table-primary">
                                    <textarea class="form-control" name="rumah_kemudi[ulasan]" placeholder="Masukkan Ulasan" rows="3" @if(!empty($readonly)) disabled @endif>{{ $inspection?->Vessel?->rumah_kemudi['ulasan'] }}</textarea>
                                    <span id="rumah_kemudi_ulasan_error" class="text-danger d-block mt-1" role="alert">
                                        @error('rumah_kemudi_ulasan')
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
                    <label class="form-label text-primary">3. Tanda Penukul Besi</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered align-middle">
                        <tr>
                            <td class="table-primary w-40">
                                <label class="form-label mb-0">Tanda Di Bahagian Laluan:</label>
                            </td>
                            <td>
                                <select class="form-select select2bs5" name="tanda_penukul_besi[bahagian_besi]" @if(!empty($readonly)) disabled @endif>
                                    <option value="">Sila Pilih</option>
                                    <option value="Ya" {{ $inspection?->Vessel?->tanda_penukul_besi['bahagian_besi'] == 'Ya' ? 'selected' : '' }}>Ya</option>
                                    <option value="Tidak" {{ $inspection?->Vessel?->tanda_penukul_besi['bahagian_besi'] == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                </select>
                                <span id="tanda_penukul_besi_bahagian_besi_error" class="text-danger d-block mt-1" role="alert">
                                    @error('tanda_penukul_besi_bahagian_besi')<strong>{{ $message }}</strong>@enderror
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="table-primary">
                                <label class="form-label mb-0">Huruf Kod Tanda:</label>
                            </td>
                            <td>
                                <input type="text" class="form-control" name="tanda_penukul_besi[kod]" 
                                    value="{{ $inspection?->Vessel?->tanda_penukul_besi['kod'] }}" @if(!empty($readonly)) disabled @endif>
                                <span id="tanda_penukul_besi_kod_error" class="text-danger d-block mt-1" role="alert">
                                    @error('tanda_penukul_besi_kod')<strong>{{ $message }}</strong>@enderror
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="table-primary">
                                <textarea class="form-control" name="tanda_penukul_besi[ulasan]" placeholder="Masukkan Ulasan" rows="3" @if(!empty($readonly)) disabled @endif>{{ $inspection?->Vessel?->tanda_penukul_besi['ulasan'] }}</textarea>
                                <span id="tanda_penukul_besi_ulasan_error" class="text-danger d-block mt-1" role="alert">
                                    @error('tanda_penukul_besi_ulasan')<strong>{{ $message }}</strong>@enderror
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-2">
                    <label class="form-label text-primary">4. No. Pendaftaran Vesel</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered align-middle">
                        <tr>
                            <td class="table-primary w-40">
                                <label class="form-label mb-0">Ditebuk:</label>
                            </td>
                            <td>
                                <select class="form-select select2bs5" name="no_pendaftaran_vesel[tebuk]" @if(!empty($readonly)) disabled @endif>
                                    <option value="">Sila Pilih</option>
                                    <option value="Ya" {{ $inspection?->Vessel?->no_pendaftaran_vesel['tebuk'] == 'Ya' ? 'selected' : '' }}>Ya</option>
                                    <option value="Tidak" {{ $inspection?->Vessel?->no_pendaftaran_vesel['tebuk'] == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                </select>
                                <span id="no_pendaftaran_vesel_tebuk_error" class="text-danger d-block mt-1" role="alert">
                                    @error('no_pendaftaran_vesel_tebuk')<strong>{{ $message }}</strong>@enderror
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="table-primary">
                                <label class="form-label mb-0">Dicat Dengan Terang:</label>
                            </td>
                            <td>
                                <select class="form-select select2bs5" name="no_pendaftaran_vesel[cat_terang]" @if(!empty($readonly)) disabled @endif>
                                    <option value="">Sila Pilih</option>
                                    <option value="Ya" {{ $inspection?->Vessel?->no_pendaftaran_vesel['cat_terang'] == 'Ya' ? 'selected' : '' }}>Ya</option>
                                    <option value="Tidak" {{ $inspection?->Vessel?->no_pendaftaran_vesel['cat_terang'] == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                </select>
                                <span id="no_pendaftaran_vesel_cat_terang_error" class="text-danger d-block mt-1" role="alert">
                                    @error('no_pendaftaran_vesel_cat_terang')<strong>{{ $message }}</strong>@enderror
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="table-primary">
                                <textarea class="form-control" name="no_pendaftaran_vesel[ulasan]" placeholder="Masukkan Ulasan" rows="3" @if(!empty($readonly)) disabled @endif>{{ $inspection?->Vessel?->no_pendaftaran_vesel['ulasan'] }}</textarea>
                                <span id="no_pendaftaran_vesel_ulasan_error" class="text-danger d-block mt-1" role="alert">
                                    @error('no_pendaftaran_vesel_ulasan')<strong>{{ $message }}</strong>@enderror
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-2">
                    <label class="form-label text-primary">5. Tinplate</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered align-middle">
                        <tr>
                            <td class="table-primary w-40">
                                <label class="form-label mb-0">Nombor Tinplate:</label>
                            </td>
                            <td>
                                <select class="form-select select2bs5" name="tinplate[nombor]" @if(!empty($readonly)) disabled @endif>
                                    <option value="">Sila Pilih</option>
                                    <option value="ada" {{ $inspection?->Vessel?->tinplate['nombor'] == 'ada' ? 'selected' : '' }}>Ada</option>
                                    <option value="tiada" {{ $inspection?->Vessel?->tinplate['nombor'] == 'tiada' ? 'selected' : '' }}>Tiada</option>
                                </select>
                                <span id="tinplate_nombor_error" class="text-danger d-block mt-1" role="alert">
                                    @error('tinplate_nombor')<strong>{{ $message }}</strong>@enderror
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="table-primary">
                                <label class="form-label mb-0">No Tinplate:</label>
                            </td>
                            <td>
                                <input type="text" class="form-control" name="tinplate[no]" value="{{ $inspection?->Vessel?->tinplate['no'] }}" @if(!empty($readonly)) disabled @endif>
                                <span id="tinplate_no_error" class="text-danger d-block mt-1" role="alert">
                                    @error('tinplate_no')<strong>{{ $message }}</strong>@enderror
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col-12 mb-2">
                    <label class="form-label text-primary">6. Quick Response (QR) Code</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered align-middle">
                        <tr>
                            <td class="table-primary w-40">
                                <label class="form-label mb-0">Dipasang:</label>
                            </td>
                            <td>
                                <select class="form-select select2bs5" name="qr_code[pasang]" @if(!empty($readonly)) disabled @endif>
                                    <option value="">Sila Pilih</option>
                                    <option value="Ya" {{ $inspection?->Vessel?->qr_code['pasang'] == 'Ya' ? 'selected' : '' }}>Ya</option>
                                    <option value="Tidak" {{ $inspection?->Vessel?->qr_code['pasang'] == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                </select>
                                <span id="qr_code_pasang_error" class="text-danger d-block mt-1" role="alert">
                                    @error('qr_code_pasang')<strong>{{ $message }}</strong>@enderror
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="table-primary">
                                <label class="form-label mb-0">Imbasan:</label>
                            </td>
                            <td>
                                <select class="form-select select2bs5" name="qr_code[imbasan]" @if(!empty($readonly)) disabled @endif>
                                    <option value="">Sila Pilih</option>
                                    <option value="Berfungsi" {{ $inspection?->Vessel?->qr_code['imbasan'] == 'Berfungsi' ? 'selected' : '' }}>Berfungsi</option>
                                    <option value="Tidak Berfungsi" {{ $inspection?->Vessel?->qr_code['imbasan'] == 'Tidak Berfungsi' ? 'selected' : '' }}>Tidak Berfungsi</option>
                                </select>
                                <span id="qr_code_imbasan_error" class="text-danger d-block mt-1" role="alert">
                                    @error('qr_code_imbasan')<strong>{{ $message }}</strong>@enderror
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="table-primary">
                                <label class="form-label mb-0">Gambar QR: <span class="text-danger">*</span></label>
                            </td>
                            <td>
                                @if($readonly)
                                    <div class="file-upload">
                                        <a href="{{ route($prefix_route.'license-file', ['id'=>$inspection?->id,'type'=>'gambar_vesel[qr]','download'=>'1']) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file',['id'=>$inspection?->id,'type'=>'gambar_vesel[qr]']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    </div>
                                @else
                                    <div class="file-upload">
                                        <label for="gambar_vesel_qr" class="file-label">Pilih Fail</label>
                                        <span id="gambar_vesel_qr_text" class="file-text">Tiada Fail Dipilih</span>
                                    </div>
                                    <small class="text-muted d-block">Format dibenarkan: JPG, PNG. Maksimum 10MB.</small>

                                    <input type="file" id="gambar_vesel_qr" name="gambar_vesel[qr]" accept="image/*" onchange="showFileName(this)">
                                @endif
                                <span id="gambar_vesel_qr_error" class="text-danger d-block mt-1" role="alert">
                                    @error('gambar_vesel_qr')<strong>{{ $message }}</strong>@enderror
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="table-primary">
                                <textarea class="form-control" name="qr_code[ulasan]" placeholder="Masukkan Ulasan" rows="3" @if(!empty($readonly)) disabled @endif>{{ $inspection?->Vessel?->qr_code['ulasan'] }}</textarea>
                                <span id="qr_code_ulasan_error" class="text-danger d-block mt-1" role="alert">
                                    @error('qr_code_ulasan')<strong>{{ $message }}</strong>@enderror
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col-12 mb-2">
                    <label class="form-label text-primary">7. (Untuk Vesel Pukat Tunda Berlesen Sahaja)</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <table class="table table-borderless align-middle">
                        <tbody>
                            <tr>
                                <td class="table-primary w-40">
                                    <label class="form-label mb-0">Jalur Putih di Rumah Kemudi <span class="text-danger">*</span>:</label>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="tunda_berlesen[putih_kemudi]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $inspection?->Vessel?->tunda_berlesen['putih_kemudi'] == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $inspection?->Vessel?->tunda_berlesen['putih_kemudi'] == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="tunda_berlesen_putih_kemudi_error" class="text-danger d-block mt-1" role="alert">
                                        @error('tunda_berlesen_putih_kemudi')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-primary">
                                    <label class="form-label mb-0">Dicat Dengan Terang <span class="text-danger">*</span>:</label>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="tunda_berlesen[cat_terang]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ya" {{ $inspection?->Vessel?->tunda_berlesen['cat_terang'] == 'Ya' ? 'selected' : '' }}>Ya</option>
                                        <option value="Tidak" {{ $inspection?->Vessel?->tunda_berlesen['cat_terang'] == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                    </select>
                                    <span id="tunda_berlesen_cat_terang_error" class="text-danger d-block mt-1" role="alert">
                                        @error('tunda_berlesen_cat_terang')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-primary">
                                    <label class="form-label mb-0">Bilangan Net Drum <span class="text-danger">*</span>:</label>
                                </td>
                                <td>
                                    <input type="text" class="form-control" name="tunda_berlesen[bilangan_net_drum]" value="{{ $inspection?->Vessel?->tunda_berlesen['bilangan_net_drum'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="tunda_berlesen_bilangan_net_drum_error" class="text-danger d-block mt-1" role="alert">
                                        @error('tunda_berlesen_bilangan_net_drum')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" class="table-primary">
                                    <textarea class="form-control" name="tunda_berlesen[ulasan]" placeholder="Masukkan Ulasan" rows="3" @if(!empty($readonly)) disabled @endif>{{ $inspection?->Vessel?->tunda_berlesen['ulasan'] ?? '' }}</textarea>
                                    <span id="tunda_berlesen_ulasan_error" class="text-danger d-block mt-1" role="alert">
                                        @error('tunda_berlesen_ulasan')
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
                    <label class="form-label text-primary">8. Ukuran Dimensi Vesel (UDV)</label>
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
                                <td class="table-primary">Panjang (m)<span class="text-danger">*</span></td>
                                <td>
                                    <input type="number" class="form-control"  id="panjang" name="ukuran_dimensi_vesel[panjang]" oninput="calculateMuatan()" value="{{ $inspection?->Vessel?->ukuran_dimensi_vesel['panjang'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_dimensi_vesel_panjang_error" class="text-danger" role="alert">
                                        @error('ukuran_dimensi_vesel_panjang')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">Lebar (m)<span class="text-danger">*</span></td>
                                <td>
                                    <input type="number" class="form-control" id="lebar" name="ukuran_dimensi_vesel[lebar]" oninput="calculateMuatan()" value="{{ $inspection?->Vessel?->ukuran_dimensi_vesel['lebar'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_dimensi_vesel_lebar_error" class="text-danger" role="alert">
                                        @error('ukuran_dimensi_vesel_lebar')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">Dalam (m)<span class="text-danger">*</span></td>
                                <td>
                                    <input type="number" class="form-control" id="dalam" name="ukuran_dimensi_vesel[dalam]" oninput="calculateMuatan()" value="{{ $inspection?->Vessel?->ukuran_dimensi_vesel['dalam'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_dimensi_vesel_dalam_error" class="text-danger" role="alert">
                                        @error('ukuran_dimensi_vesel_dalam')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">Muatan (GRT)<span class="text-danger">*</span></td>
                                <td>
                                    <input type="number" class="form-control" name="ukuran_dimensi_vesel[muatan]" id="muatan" readonly value="{{ $inspection?->Vessel?->ukuran_dimensi_vesel['muatan']  }}" @if(!empty($readonly)) disabled @endif>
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
                    <label class="form-label text-primary">9. Ukuran Geometri Vesel (UGV)</label>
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
                                <td class="table-primary">A<span class="text-danger">*</span></td>
                                <td>
                                    <input type="text" class="form-control" name="ukuran_geometri_vesel[a]" value="{{ $inspection?->Vessel?->ukuran_geometri_vesel['a']  }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_geometri_vesel_a_error" class="text-danger" role="alert">
                                        @error('ukuran_geometri_vesel_a')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">B<span class="text-danger">*</span></td>
                                <td>
                                    <input type="text" class="form-control" name="ukuran_geometri_vesel[b]" value="{{ $inspection?->Vessel?->ukuran_geometri_vesel['b']  }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_geometri_vesel_b_error" class="text-danger" role="alert">
                                        @error('ukuran_geometri_vesel_b')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">C<span class="text-danger">*</span></td>
                                <td>
                                    <input type="text" class="form-control" name="ukuran_geometri_vesel[c]" value="{{ $inspection?->Vessel?->ukuran_geometri_vesel['c']  }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_geometri_vesel_c_error" class="text-danger" role="alert">
                                        @error('ukuran_geometri_vesel_c')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">D<span class="text-danger">*</span></td>
                                <td>
                                    <input type="text" class="form-control" name="ukuran_geometri_vesel[d]" value="{{ $inspection?->Vessel?->ukuran_geometri_vesel['d']  }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_geometri_vesel_d_error" class="text-danger" role="alert">
                                        @error('ukuran_geometri_vesel_d')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">E<span class="text-danger">*</span></td>
                                <td>
                                    <input type="text" class="form-control" name="ukuran_geometri_vesel[e]" value="{{ $inspection?->Vessel?->ukuran_geometri_vesel['e']  }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ukuran_geometri_vesel_e_error" class="text-danger" role="alert">
                                        @error('ukuran_geometri_vesel_e')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">F<span class="text-danger">*</span></td>
                                <td>
                                    <input type="text" class="form-control" name="ukuran_geometri_vesel[f]" value="{{ $inspection?->Vessel?->ukuran_geometri_vesel['f']  }}" @if(!empty($readonly)) disabled @endif>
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
                    <label class="form-label text-primary">10. Gambar Vesel</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <table class="table table-borderless align-middle">
                        <tbody>
                            <tr>
                                <td style="width: 30%;" class="table-primary">
                                    <label class="form-label mb-0">Gambar Sisi Kiri</label>
                                </td>
                                <td>
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_vesel[sisi_kiri]','download'=>'1']) }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_vesel[sisi_kiri]']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <div class="file-upload">
                                            <label for="gambar_vesel_sisi_kiri" class="file-label d-block">Pilih Fail</label>
                                            <span id="gambar_vesel_sisi_kiri_text" class="file-text d-block">Tiada Fail Dipilih</span>
                                        </div>
                                        <small class="text-muted d-block">Format dibenarkan: JPG, PNG. Maksimum 10MB.</small>
                                        <input type="file" id="gambar_vesel_sisi_kiri" name="gambar_vesel[sisi_kiri]" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_vesel_sisi_kiri_error" class="text-danger" role="alert">
                                            @error('gambar_vesel_sisi_kiri')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td class="table-primary"><label class="form-label mb-0">Gambar Keseluruhan</label></td>
                                <td>
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_vesel[keseluruhan]','download'=>'1']) }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_vesel[keseluruhan]']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <div class="file-upload">
                                            <label for="gambar_vesel_keseluruhan" class="file-label d-block">Pilih Fail</label>
                                            <span id="gambar_vesel_keseluruhan_text" class="file-text d-block">Tiada Fail Dipilih</span>
                                        </div>
                                        <small class="text-muted d-block">Format dibenarkan: JPG, PNG. Maksimum 10MB.</small>
                                        <input type="file" id="gambar_vesel_keseluruhan" name="gambar_vesel[keseluruhan]" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_vesel_keseluruhan_error" class="text-danger" role="alert">
                                            @error('gambar_vesel_keseluruhan')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td class="table-primary"><label class="form-label mb-0">Gambar Sisi Kanan</label></td>
                                <td>
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_vesel[sisi_kanan]','download'=>'1']) }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_vesel[sisi_kanan]']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <div class="file-upload">
                                            <label for="gambar_vesel_sisi_kanan" class="file-label d-block">Pilih Fail</label>
                                            <span id="gambar_vesel_sisi_kanan_text" class="file-text d-block">Tiada Fail Dipilih</span>
                                        </div>
                                        <small class="text-muted d-block">Format dibenarkan: JPG, PNG. Maksimum 10MB.</small>
                                        <input type="file" id="gambar_vesel_sisi_kanan" name="gambar_vesel[sisi_kanan]" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_vesel_sisi_kanan_error" class="text-danger" role="alert">
                                            @error('gambar_vesel_sisi_kanan')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td class="table-primary"><label class="form-label mb-0">Gambar Hadapan</label></td>
                                <td>
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_vesel[hadapan]','download'=>'1']) }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_vesel[hadapan]']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <div class="file-upload">
                                            <label for="gambar_vesel_hadapan" class="file-label d-block">Pilih Fail</label>
                                            <span id="gambar_vesel_hadapan_text" class="file-text d-block">Tiada Fail Dipilih</span>
                                        </div>
                                        <small class="text-muted d-block">Format dibenarkan: JPG, PNG. Maksimum 10MB.</small>
                                        <input type="file" id="gambar_vesel_hadapan" name="gambar_vesel[hadapan]" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_vesel_hadapan_error" class="text-danger" role="alert">
                                            @error('gambar_vesel_hadapan')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td class="table-primary"><label class="form-label mb-0">Gambar Belakang</label></td>
                                <td>
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_vesel[belakang]','download'=>'1']) }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_vesel[belakang]']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <div class="file-upload">
                                            <label for="gambar_vesel_belakang" class="file-label d-block">Pilih Fail</label>
                                            <span id="gambar_vesel_belakang_text" class="file-text d-block">Tiada Fail Dipilih</span>
                                        </div>
                                        <small class="text-muted d-block">Format dibenarkan: JPG, PNG. Maksimum 10MB.</small>
                                        <input type="file" id="gambar_vesel_belakang" name="gambar_vesel[belakang]" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_vesel_belakang_error" class="text-danger" role="alert">
                                            @error('gambar_vesel_belakang')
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
        let panjangInput = document.getElementById("panjang");
        let lebarInput   = document.getElementById("lebar");
        let dalamInput   = document.getElementById("dalam");

        let panjang = parseFloat(panjangInput.value) || 0;
        let lebar   = parseFloat(lebarInput.value) || 0;
        let dalam   = parseFloat(dalamInput.value) || 0;

        let muatan = (panjang * lebar * dalam * 0.8) / 2.83;

        panjangInput.value = panjang.toFixed(2);
        lebarInput.value   = lebar.toFixed(2);
        dalamInput.value   = dalam.toFixed(2);

        document.getElementById("muatan").value = muatan.toFixed(2);
    }

</script>

